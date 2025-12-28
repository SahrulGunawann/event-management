<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class GetTagsRequest extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GetTagsRequest::class, 'Google_Service_CloudMemorystoreforMemcached_GetTagsRequest');
