# SQL Dump for wgarticle module
# PhpMyAdmin Version: 4.0.4
# https://www.phpmyadmin.net
#
# Host: localhost
# Generated on: Tue Oct 13, 2026 to 15:58:16
# Server version: 9.1.0
# PHP Version: 8.4.25

#
# Structure table for `wgarticle_category` 8
#

CREATE TABLE `wgarticle_category` (
  `id`            INT(8)          UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(255)    NOT NULL DEFAULT '',
  `slug`          VARCHAR(255)    NOT NULL DEFAULT '',
  `descr`         TEXT            NOT NULL ,
  `image`         VARCHAR(255)    NOT NULL DEFAULT '',
  `image_pos`     INT(1)          NOT NULL DEFAULT '0',
  `sort`          VARCHAR(255)    NOT NULL DEFAULT '',
  `weight`        INT(10)         NOT NULL DEFAULT '0',
  `date_modified` INT(11)         NOT NULL DEFAULT '0',
  `submitter`     INT(10)         NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

#
# Structure table for `wgarticle_article` 10
#

CREATE TABLE `wgarticle_article` (
  `id`                  INT(8)          UNSIGNED NOT NULL AUTO_INCREMENT,
  `catid`               INT(8)          NOT NULL DEFAULT '0',
  `title`               VARCHAR(255)    NOT NULL DEFAULT '',
  `slug`                VARCHAR(255)    NOT NULL DEFAULT '',
  `body`                TEXT            NOT NULL ,
  `image`               VARCHAR(255)    NOT NULL DEFAULT '',
  `image_pos`           INT(1)          NOT NULL DEFAULT '0',
  `status`              INT(1)          NOT NULL DEFAULT '0',
  `date_publish_from`   INT(11)         NOT NULL DEFAULT '0',
  `date_publish_to`     BIGINT          NOT NULL DEFAULT '0',
  `weight`              INT(10)         NOT NULL DEFAULT '0',
  `date_created`        INT(11)         NOT NULL DEFAULT '0',
  `date_modified`       INT(11)         NOT NULL DEFAULT '0',
  `submitter`           INT(10)         NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

