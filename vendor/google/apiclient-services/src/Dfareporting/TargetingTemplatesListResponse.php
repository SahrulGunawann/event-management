<?php


namespace Google\Service\Dfareporting;

class TargetingTemplatesListResponse extends \Google\Collection
{
  protected $collection_key = 'targetingTemplates';
  
  public $kind;
  
  public $nextPageToken;
  protected $targetingTemplatesType = TargetingTemplate::class;
  protected $targetingTemplatesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTargetingTemplates($targetingTemplates)
  {
    $this->targetingTemplates = $targetingTemplates;
  }
  
  public function getTargetingTemplates()
  {
    return $this->targetingTemplates;
  }
}


class_alias(TargetingTemplatesListResponse::class, 'Google_Service_Dfareporting_TargetingTemplatesListResponse');
