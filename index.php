<?php
/**
 * TransmitMail
 *
 * @package   TransmitMail
 * @license   MIT License
 * @copyright TAGAWA Takao, dounokouno@gmail.com
 * @link      https://github.com/dounokouno/TransmitMail
 */

// ini_set("display_errors", On);
// error_reporting(E_ALL);

// require_once './lib/TransmitMail.php';
// $tm = new TransmitMail('./config/mail-config.php');

// $tm->run();

require_once 'lib/TransmitMail.php';
$tm = new TransmitMail();
$tm->init('config/config.php');
$tm->run();