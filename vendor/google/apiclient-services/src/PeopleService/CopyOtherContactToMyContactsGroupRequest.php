<?php


namespace Google\Service\PeopleService;

class CopyOtherContactToMyContactsGroupRequest extends \Google\Collection
{
  protected $collection_key = 'sources';
  
  public $copyMask;
  
  public $readMask;
  
  public $sources;

  
  public function setCopyMask($copyMask)
  {
    $this->copyMask = $copyMask;
  }
  
  public function getCopyMask()
  {
    return $this->copyMask;
  }
  
  public function setReadMask($readMask)
  {
    $this->readMask = $readMask;
  }
  
  public function getReadMask()
  {
    return $this->readMask;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(CopyOtherContactToMyContactsGroupRequest::class, 'Google_Service_PeopleService_CopyOtherContactToMyContactsGroupRequest');
