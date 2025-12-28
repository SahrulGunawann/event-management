<?php


namespace Google\Service\Spanner;

class BatchCreateSessionsRequest extends \Google\Model
{
  
  public $sessionCount;
  protected $sessionTemplateType = Session::class;
  protected $sessionTemplateDataType = '';

  
  public function setSessionCount($sessionCount)
  {
    $this->sessionCount = $sessionCount;
  }
  
  public function getSessionCount()
  {
    return $this->sessionCount;
  }
  
  public function setSessionTemplate(Session $sessionTemplate)
  {
    $this->sessionTemplate = $sessionTemplate;
  }
  
  public function getSessionTemplate()
  {
    return $this->sessionTemplate;
  }
}


class_alias(BatchCreateSessionsRequest::class, 'Google_Service_Spanner_BatchCreateSessionsRequest');
