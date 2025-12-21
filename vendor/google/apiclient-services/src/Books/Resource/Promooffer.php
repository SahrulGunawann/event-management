<?php


namespace Google\Service\Books\Resource;

use Google\Service\Books\BooksEmpty;
use Google\Service\Books\Offers;


class Promooffer extends \Google\Service\Resource
{
  
  public function accept($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('accept', [$params], BooksEmpty::class);
  }
  
  public function dismiss($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('dismiss', [$params], BooksEmpty::class);
  }
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Offers::class);
  }
}


class_alias(Promooffer::class, 'Google_Service_Books_Resource_Promooffer');
