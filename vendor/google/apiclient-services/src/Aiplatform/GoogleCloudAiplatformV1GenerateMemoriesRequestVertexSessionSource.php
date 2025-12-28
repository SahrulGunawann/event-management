<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateMemoriesRequestVertexSessionSource extends \Google\Model
{
  
  public $endTime;
  
  public $session;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudAiplatformV1GenerateMemoriesRequestVertexSessionSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateMemoriesRequestVertexSessionSource');
