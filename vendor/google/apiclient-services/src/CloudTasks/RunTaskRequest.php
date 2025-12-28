<?php


namespace Google\Service\CloudTasks;

class RunTaskRequest extends \Google\Model
{
  
  public const RESPONSE_VIEW_VIEW_UNSPECIFIED = 'VIEW_UNSPECIFIED';
  
  public const RESPONSE_VIEW_BASIC = 'BASIC';
  
  public const RESPONSE_VIEW_FULL = 'FULL';
  
  public $responseView;

  
  public function setResponseView($responseView)
  {
    $this->responseView = $responseView;
  }
  
  public function getResponseView()
  {
    return $this->responseView;
  }
}


class_alias(RunTaskRequest::class, 'Google_Service_CloudTasks_RunTaskRequest');
