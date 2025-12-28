<?php


namespace Google\Service\Compute;

class CustomErrorResponsePolicyCustomErrorResponseRule extends \Google\Collection
{
  protected $collection_key = 'matchResponseCodes';
  
  public $matchResponseCodes;
  
  public $overrideResponseCode;
  
  public $path;

  
  public function setMatchResponseCodes($matchResponseCodes)
  {
    $this->matchResponseCodes = $matchResponseCodes;
  }
  
  public function getMatchResponseCodes()
  {
    return $this->matchResponseCodes;
  }
  
  public function setOverrideResponseCode($overrideResponseCode)
  {
    $this->overrideResponseCode = $overrideResponseCode;
  }
  
  public function getOverrideResponseCode()
  {
    return $this->overrideResponseCode;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(CustomErrorResponsePolicyCustomErrorResponseRule::class, 'Google_Service_Compute_CustomErrorResponsePolicyCustomErrorResponseRule');
