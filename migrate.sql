-- The database is called weconnectu_app
CREATE DATABASE IF NOT EXISTS `weconnectu_app` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create contacts table
CREATE TABLE `contacts` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `phone` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
    `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Seed data with AI generated contacts
INSERT INTO `contacts` (`name`,`phone`,`email`,`message`)
VALUES
    ("Dexter Watson","+27835016351","enim@aol.net","lacus. Etiam bibendum fermentum metus. Aenean sed pede nec ante"),
    ("Hakeem Lott","+27801770348","urna@icloud.couk","Nunc lectus pede, ultrices a, auctor non, feugiat nec, diam."),
    ("Nelle Fox","+27658220448","iaculis.nec@aol.org","condimentum eget, volutpat ornare, facilisis eget, ipsum. Donec sollicitudin adipiscing"),
    ("Zane Tyler","+27688533257","at.arcu@icloud.couk","sed, facilisis vitae, orci. Phasellus dapibus quam quis diam. Pellentesque"),
    ("Nola Lewis","+27816992133","ultrices.mauris@protonmail.edu","placerat, orci lacus vestibulum lorem, sit amet ultricies sem magna"),
    ("Sylvia Pearson","+27813937933","gravida@outlook.net","magna nec quam. Curabitur vel lectus. Cum sociis natoque penatibus"),
    ("Preston Abbott","+27782784760","sagittis.lobortis@aol.com","ut odio vel est tempor bibendum. Donec felis orci, adipiscing"),
    ("Jesse Crane","+27794498605","risus.nunc@icloud.net","ornare lectus justo eu arcu. Morbi sit amet massa. Quisque"),
    ("Anne Walters","+27849574503","vel.convallis@protonmail.com","enim, sit amet ornare lectus justo eu arcu. Morbi sit"),
    ("Deborah Medina","+27844124149","nisl.nulla@yahoo.couk","velit. Cras lorem lorem, luctus ut, pellentesque eget, dictum placerat,"),
    ("Britanney Blair","+27838218545","nonummy.ultricies@yahoo.edu","non, lobortis quis, pede. Suspendisse dui. Fusce diam nunc, ullamcorper"),
    ("Quyn Pollard","+27682371285","nostra.per@icloud.com","gravida sit amet, dapibus id, blandit at, nisi. Cum sociis"),
    ("Clarke Oliver","+27776122877","ac.sem.ut@protonmail.net","nunc nulla vulputate dui, nec tempus mauris erat eget ipsum."),
    ("Sydney Kirk","+27857545394","cum@protonmail.org","a, malesuada id, erat. Etiam vestibulum massa rutrum magna. Cras"),
    ("Devin Ramsey","+27670367853","eu.sem@hotmail.org","in, hendrerit consectetuer, cursus et, magna. Praesent interdum ligula eu"),
    ("Felix Padilla","+27875215806","eu.tempor.erat@icloud.couk","risus. Donec egestas. Aliquam nec enim. Nunc ut erat. Sed"),
    ("Marah Jacobson","+27653141186","sit@protonmail.org","pharetra. Quisque ac libero nec ligula consectetuer rhoncus. Nullam velit"),
    ("Benjamin Campbell","+27719812368","pellentesque.massa.lobortis@outlook.net","adipiscing elit. Etiam laoreet, libero et tristique pellentesque, tellus sem"),
    ("Hasad Burt","+27826841467","sed@protonmail.edu","sociosqu ad litora torquent per conubia nostra, per inceptos hymenaeos."),
    ("Kessie Heath","+27735977323","feugiat.sed@protonmail.couk","ante. Maecenas mi felis, adipiscing fringilla, porttitor vulputate, posuere vulputate,"),
    ("Cameron Coleman","+27785892681","tincidunt@hotmail.ca","at, iaculis quis, pede. Praesent eu dui. Cum sociis natoque"),
    ("Craig Sears","+27892306176","eget.massa@aol.net","vel nisl. Quisque fringilla euismod enim. Etiam gravida molestie arcu."),
    ("Chase Mcclure","+27765866563","sapien@icloud.net","luctus aliquet odio. Etiam ligula tortor, dictum eu, placerat eget,"),
    ("Micah Delaney","+27688554652","suspendisse@google.couk","aliquet. Phasellus fermentum convallis ligula. Donec luctus aliquet odio. Etiam"),
    ("Brenna Glass","+27881952937","egestas@icloud.org","laoreet ipsum. Curabitur consequat, lectus sit amet luctus vulputate, nisi"),
    ("Scott Franco","+27830151106","pede.cras@aol.com","risus. Quisque libero lacus, varius et, euismod et, commodo at,"),
    ("Shellie Colon","+27602037786","tellus@google.org","pretium et, rutrum non, hendrerit id, ante. Nunc mauris sapien,"),
    ("Willa Monroe","+27613691564","nisl.nulla@protonmail.couk","auctor velit. Aliquam nisl. Nulla eu neque pellentesque massa lobortis"),
    ("Vanna Garner","+27704011518","phasellus@yahoo.ca","aliquet molestie tellus. Aenean egestas hendrerit neque. In ornare sagittis"),
    ("Madeline Bass","+27803485355","orci.consectetuer.euismod@aol.edu","rutrum. Fusce dolor quam, elementum at, egestas a, scelerisque sed,"),
    ("Dante Cain","+27858136052","mollis.dui.in@aol.ca","magna sed dui. Fusce aliquam, enim nec tempus scelerisque, lorem"),
    ("Hedley Bates","+27744128153","lacus@outlook.edu","cursus et, magna. Praesent interdum ligula eu enim. Etiam imperdiet"),
    ("Steel Mullins","+27847437042","orci.ut@hotmail.edu","ipsum dolor sit amet, consectetuer adipiscing elit. Etiam laoreet, libero"),
    ("Summer Kinney","+27711438682","eu.erat.semper@hotmail.ca","lobortis mauris. Suspendisse aliquet molestie tellus. Aenean egestas hendrerit neque."),
    ("Caleb Nelson","+27743227263","ornare.fusce@google.com","est. Mauris eu turpis. Nulla aliquet. Proin velit. Sed malesuada");