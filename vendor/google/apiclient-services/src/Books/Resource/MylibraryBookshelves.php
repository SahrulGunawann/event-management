<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\BooksEmpty;
use Google\Service\Books\Bookshelf;
use Google\Service\Books\Bookshelves as BookshelvesModel;


class MylibraryBookshelves extends \Google\Service\Resource
{
  
  public function addVolume($shelf, $volumeId, $optParams = [])
  {
    $params = ['shelf' => $shelf, 'volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('addVolume', [$params], BooksEmpty::class);
  }
  
  public function clearVolumes($shelf, $optParams = [])
  {
    $params = ['shelf' => $shelf];
    $params = array_merge($params, $optParams);
    return $this->call('clearVolumes', [$params], BooksEmpty::class);
  }
  
  public function get($shelf, $optParams = [])
  {
    $params = ['shelf' => $shelf];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Bookshelf::class);
  }
  
  public function listMylibraryBookshelves($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BookshelvesModel::class);
  }
  
  public function moveVolume($shelf, $volumeId, $volumePosition, $optParams = [])
  {
    $params = ['shelf' => $shelf, 'volumeId' => $volumeId, 'volumePosition' => $volumePosition];
    $params = array_merge($params, $optParams);
    return $this->call('moveVolume', [$params], BooksEmpty::class);
  }
  
  public function removeVolume($shelf, $volumeId, $optParams = [])
  {
    $params = ['shelf' => $shelf, 'volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('removeVolume', [$params], BooksEmpty::class);
  }
}


class_alias(MylibraryBookshelves::class, 'Google_Service_Books_Resource_MylibraryBookshelves');
