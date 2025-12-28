<?php


namespace Google\Service\Dataproc;

class ListSessionTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'sessionTemplates';
  
  public $nextPageToken;
  protected $sessionTemplatesType = SessionTemplate::class;
  protected $sessionTemplatesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSessionTemplates($sessionTemplates)
  {
    $this->sessionTemplates = $sessionTemplates;
  }
  
  public function getSessionTemplates()
  {
    return $this->sessionTemplates;
  }
}


class_alias(ListSessionTemplatesResponse::class, 'Google_Service_Dataproc_ListSessionTemplatesResponse');
