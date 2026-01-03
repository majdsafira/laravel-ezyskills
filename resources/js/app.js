import './bootstrap';

const userIdMeta = document.querySelector('meta[name="user-id"]');
const userRoleMeta = document.querySelector('meta[name="user-role"]');

if (userIdMeta && userRoleMeta) {
    const userId = userIdMeta.content;
    const role = userRoleMeta.content;

    console.log(`Initializing Echo for User ${userId} (${role})`);

    if (role === 'teacher') {
        window.Echo.private(`teacher.${userId}`)
            .listen('EnrollmentRequested', (e) => {
                console.log('Enrollment Requested:', e);
                if (window.Swal) {
                    window.Swal.fire({
                        title: 'New Enrollment Request!',
                        text: `${e.student_name} has requested to enroll in ${e.course_title}`,
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'View Course'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = `/courses/${e.course_slug}`;
                        }
                    });
                } else {
                    alert(`New Enrollment Request: ${e.student_name} for ${e.course_title}`);
                }
            });
    } else if (role === 'student') {
        window.Echo.private(`student.${userId}`)
            .listen('EnrollmentApproved', (e) => {
                console.log('Enrollment Approved:', e);
                if (window.Swal) {
                    window.Swal.fire({
                        title: 'Enrollment Approved!',
                        text: e.message,
                        icon: 'success',
                        confirmButtonText: 'Go to Course'
                    }).then((result) => {
                         if (result.isConfirmed) {
                            window.location.href = `/courses/${e.course_id}`;
                        }
                    });
                } else {
                    alert(e.message);
                }
            });
    }
}
