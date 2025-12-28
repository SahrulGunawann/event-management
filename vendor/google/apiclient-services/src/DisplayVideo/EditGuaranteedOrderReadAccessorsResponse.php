<?php


namespace Google\Service\DisplayVideo;

class EditGuaranteedOrderReadAccessorsResponse extends \Google\Collection
{
  protected $collection_key = 'readAdvertiserIds';
  
  public $readAccessInherited;
  
  public $readAdvertiserIds;

  
  public function setReadAccessInherited($readAccessInherited)
  {
    $this->readAccessInherited = $readAccessInherited;
  }
  
  public function getReadAccessInherited()
  {
    return $this->readAccessInherited;
  }
  
  public function setReadAdvertiserIds($readAdvertiserIds)
  {
    $this->readAdvertiserIds = $readAdvertiserIds;
  }
  
  public function getReadAdvertiserIds()
  {
    return $this->readAdvertiserIds;
  }
}


class_alias(EditGuaranteedOrderReadAccessorsResponse::class, 'Google_Service_DisplayVideo_EditGuaranteedOrderReadAccessorsResponse');
