@auth
@php
    $subscribedCourseIds = [];
    if(Auth::check()) {
        if(Auth::user()->role === 'teacher') {
            $subscribedCourseIds = Auth::user()->teachingCourses()->pluck('id')->toArray();
        } else {
            // Only approved courses for chat notifications
            $subscribedCourseIds = Auth::user()->enrolledCourses()->wherePivot('course_user.status', 'approved')->pluck('courses.id')->toArray();
        }
    }
@endphp
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userId = "{{ Auth::id() }}";
        const role = "{{ Auth::user()->role }}";
        const subscribedCourses = @json($subscribedCourseIds);

        if (window.Echo) {
            // Chat Notifications (Global)
            if (subscribedCourses.length > 0) {
                console.log('Subscribing to chat channels:', subscribedCourses);
                subscribedCourses.forEach(courseId => {
                    window.Echo.private(`chat.course.${courseId}`)
                        .listen('.MessageSent', (e) => {
                            // Don't notify the sender
                            if (parseInt(e.user_id) !== parseInt(userId)) {
                                console.log('New Message received:', e);
                                if (window.Swal) {
                                    const Toast = Swal.mixin({
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 5000,
                                        timerProgressBar: true,
                                        didOpen: (toast) => {
                                            toast.addEventListener('mouseenter', Swal.stopTimer)
                                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                                        }
                                    });

                                    Toast.fire({
                                        icon: 'info',
                                        title: e.course_title,
                                        text: `${e.user_name}: ${e.content.substring(0, 30)}${e.content.length > 30 ? '...' : ''}`,
                                        showConfirmButton: true,
                                        confirmButtonText: 'Go to Chat',
                                        confirmButtonColor: '#3085d6',
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = `/courses/${e.course_id}/chat`;
                                        }
                                    });
                                }
                            }
                        });
                });
            }

            if (role === 'teacher') {
                console.log(`Initializing teacher notifications for user ${userId}`);
                const channel = window.Echo.private(`teacher.${userId}`);
                
                channel.listen('.EnrollmentRequested', (e) => {
                    console.log('EnrollmentRequested received:', e);
                    
                    if (window.Swal) {
                        window.Swal.fire({
                            title: 'New Enrollment Request!',
                            text: `${e.student_name} has requested to enroll in ${e.course_title}`,
                            icon: 'info',
                            showDenyButton: true,
                            showCancelButton: true,
                            confirmButtonColor: '#10B981', // Green for Approve
                            denyButtonColor: '#EF4444',   // Red for Reject
                            cancelButtonColor: '#6B7280', // Gray for Cancel
                            confirmButtonText: '<i class="fa-solid fa-check mr-2"></i>Approve',
                            denyButtonText: '<i class="fa-solid fa-xmark mr-2"></i>Reject',
                            cancelButtonText: 'View Course',
                            footer: '<a href="/courses/' + (e.course_slug || e.course_id) + '" class="text-brand-blue hover:underline">View Course Details</a>'
                        }).then((result) => {
                            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                            const headers = {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            };

                            if (result.isConfirmed) {
                                // Approve
                                console.log(`Approving student ${e.student_id} for course ${e.course_id}`);
                                fetch(`/courses/${e.course_id}/students/${e.student_id}/approve`, {
                                    method: 'POST',
                                    headers: headers
                                })
                                .then(response => {
                                    console.log('Approve response status:', response.status);
                                    if (!response.ok) {
                                        return response.text().then(text => {
                                            throw new Error(`Request failed: ${response.status} ${response.statusText}\n${text}`);
                                        });
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    console.log('Approve response data:', data);
                                    Swal.fire('Approved!', `Student has been enrolled in ${e.course_title}.`, 'success');
                                })
                                .catch(error => {
                                    console.error('Approve Error:', error);
                                    Swal.fire('Error!', 'Failed to approve. Check console for details.', 'error');
                                });

                            } else if (result.isDenied) {
                                // Reject
                                console.log(`Rejecting student ${e.student_id} for course ${e.course_id}`);
                                fetch(`/courses/${e.course_id}/students/${e.student_id}/reject`, {
                                    method: 'POST',
                                    headers: headers
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        throw new Error('Network response was not ok');
                                    }
                                    return response.json();
                                })
                                .then(data => {
                                    Swal.fire('Rejected', 'Enrollment request has been rejected.', 'info');
                                })
                                .catch(error => {
                                    console.error('Reject Error:', error);
                                    Swal.fire('Error!', 'Failed to reject. Check console for details.', 'error');
                                });
                            } else if (result.dismiss === Swal.DismissReason.cancel) {
                                // View Course (Cancel button acts as View Course now based on common UX, 
                                // or we can keep Cancel as close and make View Course the third option?
                                // User asked for Approve or Reject.
                                // Let's keep "Cancel" as just closing the modal, and add a link in footer or a third button?
                                // SweetAlert supports 3 buttons: confirm, deny, cancel.
                                // I'll use Cancel as "Later" (Close) and maybe add a link or just stick to Approve/Reject.
                                // User said: "change this to approve or reject".
                                // So primary actions are Approve/Reject.
                                // I will repurpose the "Cancel" button to just close, or remove it if not needed.
                                // But having a way to dismiss without action is good.
                                // Let's stick to the code above: Confirm=Approve, Deny=Reject, Cancel=View Course (navigates).
                                const routeParam = e.course_slug || e.course_id;
                                window.location.href = `/courses/${routeParam}`;
                            }
                        });
                    } else {
                        alert(`New Enrollment Request: ${e.student_name} for ${e.course_title}`);
                    }
                });
                
                console.log(`Subscribed to teacher.${userId}`);

            } else if (role === 'student') {
                console.log(`Initializing student notifications for user ${userId}`);
                const channel = window.Echo.private(`student.${userId}`);

                channel.listen('.EnrollmentApproved', (e) => {
                    console.log('EnrollmentApproved received:', e);
                     if (window.Swal) {
                        window.Swal.fire({
                            title: 'Enrollment Approved!',
                            text: e.message,
                            icon: 'success',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'Go to Course'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                const routeParam = e.course_slug || e.course_id;
                                window.location.href = `/courses/${routeParam}`;
                            }
                        });
                    } else {
                        alert(`Enrollment Approved: ${e.message}`);
                    }
                });
                console.log(`Subscribed to student.${userId}`);
            }
        } else {
            console.error('Laravel Echo is not loaded');
        }
    });
</script>
@endauth
