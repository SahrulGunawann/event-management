<?php


namespace Google\Service\ServiceNetworking;

class ConsumerProject extends \Google\Model
{
  
  public $projectNum;

  
  public function setProjectNum($projectNum)
  {
    $this->projectNum = $projectNum;
  }
  
  public function getProjectNum()
  {
    return $this->projectNum;
  }
}


class_alias(ConsumerProject::class, 'Google_Service_ServiceNetworking_ConsumerProject');
