<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedJustification extends \Google\Collection
{
  protected $collection_key = 'topics';
  
  public $actionTime;
  
  public $actionType;
  protected $documentOwnerType = AppsDynamiteSharedJustificationPerson::class;
  protected $documentOwnerDataType = '';
  
  public $topics;

  
  public function setActionTime($actionTime)
  {
    $this->actionTime = $actionTime;
  }
  
  public function getActionTime()
  {
    return $this->actionTime;
  }
  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setDocumentOwner(AppsDynamiteSharedJustificationPerson $documentOwner)
  {
    $this->documentOwner = $documentOwner;
  }
  
  public function getDocumentOwner()
  {
    return $this->documentOwner;
  }
  
  public function setTopics($topics)
  {
    $this->topics = $topics;
  }
  
  public function getTopics()
  {
    return $this->topics;
  }
}


class_alias(AppsDynamiteSharedJustification::class, 'Google_Service_CloudSearch_AppsDynamiteSharedJustification');
