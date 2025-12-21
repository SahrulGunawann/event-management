<?php


namespace Google\Service\Libraryagent\Resource;

use Google\Service\Libraryagent\GoogleExampleLibraryagentV1Book;
use Google\Service\Libraryagent\GoogleExampleLibraryagentV1ListBooksResponse;


class ShelvesBooks extends \Google\Service\Resource
{
  
  public function borrow($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('borrow', [$params], GoogleExampleLibraryagentV1Book::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleExampleLibraryagentV1Book::class);
  }
  
  public function listShelvesBooks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleExampleLibraryagentV1ListBooksResponse::class);
  }
  
  public function returnShelvesBooks($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('return', [$params], GoogleExampleLibraryagentV1Book::class);
  }
}


class_alias(ShelvesBooks::class, 'Google_Service_Libraryagent_Resource_ShelvesBooks');
