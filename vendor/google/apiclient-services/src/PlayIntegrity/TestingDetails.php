<?php


namespace Google\Service\PlayIntegrity;

class TestingDetails extends \Google\Model
{
  
  public $isTestingResponse;

  
  public function setIsTestingResponse($isTestingResponse)
  {
    $this->isTestingResponse = $isTestingResponse;
  }
  
  public function getIsTestingResponse()
  {
    return $this->isTestingResponse;
  }
}


class_alias(TestingDetails::class, 'Google_Service_PlayIntegrity_TestingDetails');
