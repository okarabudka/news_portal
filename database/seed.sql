-- Demo content, loaded once into an empty database.

INSERT INTO news (id, title, short_content, content, author_name, date) VALUES
(1, 'City library opens a new reading hall',
 'The renovated hall on the second floor has 80 seats, long opening hours and free Wi-Fi.',
 'After six months of renovation the city library has opened its new reading hall. The room on the second floor offers 80 seats, power sockets at every desk and free Wi-Fi. It is open from 8 a.m. to 10 p.m. on weekdays and from 10 a.m. to 6 p.m. at weekends. Students can book group tables online.',
 'Anna Weber', '2026-11-02 09:15:00'),
(2, 'Weekend market moves to the river bank',
 'From December the farmers'' market takes place on the promenade instead of the old square.',
 'The weekend farmers'' market is moving. Starting in December, around forty stalls will set up on the river promenade every Saturday from 7 a.m. to 1 p.m. The organisers say the new place has more room, better access for delivery vans and a bus stop right next to it. The old square will be redesigned next year.',
 'Jonas Becker', '2026-11-09 14:40:00'),
(3, 'Local school wins regional robotics contest',
 'A team of five pupils built a robot that sorts recycling by material.',
 'Five pupils from the local secondary school have won the regional robotics contest. Their robot recognises plastic, glass and paper with a camera and sorts them into separate bins. The team now goes to the national final in spring. The school plans an open day where visitors can watch the robot at work.',
 'Maria Schulz', '2026-11-16 11:05:00');

INSERT INTO comments (post_id, comment_text, author, author_mail, author_website, date) VALUES
(1, 'Great news, the old hall was always full during exams.', 'Lena', 'lena@example.com', '', '2026-11-02 12:30:00'),
(1, 'Are the group tables free to book?', 'Tom', 'tom@example.com', 'https://example.com', '2026-11-03 08:10:00'),
(2, 'Much better place, I hope the coffee stall comes along.', 'Peter', 'peter@example.com', '', '2026-11-10 07:55:00'),
(3, 'Congratulations to the team!', 'Sofia', 'sofia@example.com', '', '2026-11-16 18:20:00');
