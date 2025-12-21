<?php


namespace Google\Service\Libraryagent\Resource;

use Google\Service\Libraryagent\GoogleExampleLibraryagentV1ListShelvesResponse;
use Google\Service\Libraryagent\GoogleExampleLibraryagentV1Shelf;


class Shelves extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleExampleLibraryagentV1Shelf::class);
  }
  
  public function listShelves($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleExampleLibraryagentV1ListShelvesResponse::class);
  }
}


class_alias(Shelves::class, 'Google_Service_Libraryagent_Resource_Shelves');
