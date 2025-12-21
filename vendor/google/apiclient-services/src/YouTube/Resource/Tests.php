<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\TestItem;


class Tests extends \Google\Service\Resource
{
  
  public function insert($part, TestItem $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], TestItem::class);
  }
}


class_alias(Tests::class, 'Google_Service_YouTube_Resource_Tests');
