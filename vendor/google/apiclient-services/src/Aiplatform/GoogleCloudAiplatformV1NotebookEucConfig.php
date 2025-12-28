<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookEucConfig extends \Google\Model
{
  
  public $bypassActasCheck;
  
  public $eucDisabled;

  
  public function setBypassActasCheck($bypassActasCheck)
  {
    $this->bypassActasCheck = $bypassActasCheck;
  }
  
  public function getBypassActasCheck()
  {
    return $this->bypassActasCheck;
  }
  
  public function setEucDisabled($eucDisabled)
  {
    $this->eucDisabled = $eucDisabled;
  }
  
  public function getEucDisabled()
  {
    return $this->eucDisabled;
  }
}


class_alias(GoogleCloudAiplatformV1NotebookEucConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookEucConfig');
