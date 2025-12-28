<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\BooksCloudloadingResource;
use Google\Service\Books\BooksEmpty;


class Cloudloading extends \Google\Service\Resource
{
  
  public function addBook($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('addBook', [$params], BooksCloudloadingResource::class);
  }
  
  public function deleteBook($volumeId, $optParams = [])
  {
    $params = ['volumeId' => $volumeId];
    $params = array_merge($params, $optParams);
    return $this->call('deleteBook', [$params], BooksEmpty::class);
  }
  
  public function updateBook(BooksCloudloadingResource $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateBook', [$params], BooksCloudloadingResource::class);
  }
}


class_alias(Cloudloading::class, 'Google_Service_Books_Resource_Cloudloading');
