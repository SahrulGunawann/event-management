<?php


namespace Google\Service\CloudBuild;

class RunBuildTriggerRequest extends \Google\Model
{
  
  public $projectId;
  protected $sourceType = RepoSource::class;
  protected $sourceDataType = '';
  
  public $triggerId;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setSource(RepoSource $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
}


class_alias(RunBuildTriggerRequest::class, 'Google_Service_CloudBuild_RunBuildTriggerRequest');
