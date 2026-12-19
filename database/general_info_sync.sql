-- Sync general_info (Admin > Settings > General Information) with the contact details the website
-- actually uses. The public site now READS these values, so keep them correct. Run once per environment.
SET NAMES utf8mb4;
UPDATE `general_info` SET
  `email`           = 'kiarabatteryclinic@gmail.com',
  `mobile_number`   = '+91 90038 11107',
  `phone_number`    = '+91 90038 11107',
  `address`         = '36, 9th Street, Tatabad, Coimbatore - 641 012, Tamil Nadu',
  `map_link`        = 'https://maps.app.goo.gl/ttQckMunQZZrcVq66',
  `iframe_link`     = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15665.17108440508!2d76.95057651842914!3d11.016646545277444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba85941c2c37c57%3A0x576f8c02f3adb39a!2sKiara%20battery!5e0!3m2!1sen!2sin!4v1779637571927!5m2!1sen!2sin',
  `whatsapp_number` = '919003811107',
  `whatsapp_link`   = 'https://wa.link/w646lw',
  `instagram_link`  = 'https://www.instagram.com/kiara_battery_clinic/',
  `facebook_link`   = '',
  `youtube_link`    = '',
  `twitter_link`    = '',
  `linkedin_link`   = ''
WHERE `id` = 1;
