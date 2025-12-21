<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\Bookshelf;
use Google\Service\Books\Bookshelves as BookshelvesModel;


class Bookshelves extends \Google\Service\Resource
{
  
  public function get($userId, $shelf, $optParams = [])
  {
    $params = ['userId' => $userId, 'shelf' => $shelf];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Bookshelf::class);
  }
  
  public function listBookshelves($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BookshelvesModel::class);
  }
}


class_alias(Bookshelves::class, 'Google_Service_Books_Resource_Bookshelves');
