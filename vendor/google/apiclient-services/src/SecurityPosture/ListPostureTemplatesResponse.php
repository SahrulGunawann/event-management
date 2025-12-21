<?php


namespace Google\Service\SecurityPosture;

class ListPostureTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'postureTemplates';
  
  public $nextPageToken;
  protected $postureTemplatesType = PostureTemplate::class;
  protected $postureTemplatesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPostureTemplates($postureTemplates)
  {
    $this->postureTemplates = $postureTemplates;
  }
  
  public function getPostureTemplates()
  {
    return $this->postureTemplates;
  }
}


class_alias(ListPostureTemplatesResponse::class, 'Google_Service_SecurityPosture_ListPostureTemplatesResponse');
