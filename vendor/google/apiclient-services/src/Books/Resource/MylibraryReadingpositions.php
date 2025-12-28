<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\BooksEmpty;
use Google\Service\Books\ReadingPosition;


class MylibraryReadingpositions extends \Google\Service\Resource
{
  
  public function get($volumeId, $optParams = [])
  {
    $params = ['volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReadingPosition::class);
  }
  
  public function setPosition($volumeId, $position, $timestamp, $optParams = [])
  {
    $params = ['volumeId' => $volumeId, 'position' => $position, 'timestamp' => $timestamp];
    $params = array_merge($params, $optParams);
    return $this->call('setPosition', [$params], BooksEmpty::class);
  }
}


class_alias(MylibraryReadingpositions::class, 'Google_Service_Books_Resource_MylibraryReadingpositions');
