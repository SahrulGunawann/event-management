<?php


namespace Google\Service\PlayIntegrity;

class PcTestingDetails extends \Google\Model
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


class_alias(PcTestingDetails::class, 'Google_Service_PlayIntegrity_PcTestingDetails');
