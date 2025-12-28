<?php


namespace Google\Service\AlertCenter;

class MatchInfo extends \Google\Model
{
  protected $predefinedDetectorType = PredefinedDetectorInfo::class;
  protected $predefinedDetectorDataType = '';
  protected $userDefinedDetectorType = UserDefinedDetectorInfo::class;
  protected $userDefinedDetectorDataType = '';

  
  public function setPredefinedDetector(PredefinedDetectorInfo $predefinedDetector)
  {
    $this->predefinedDetector = $predefinedDetector;
  }
  
  public function getPredefinedDetector()
  {
    return $this->predefinedDetector;
  }
  
  public function setUserDefinedDetector(UserDefinedDetectorInfo $userDefinedDetector)
  {
    $this->userDefinedDetector = $userDefinedDetector;
  }
  
  public function getUserDefinedDetector()
  {
    return $this->userDefinedDetector;
  }
}


class_alias(MatchInfo::class, 'Google_Service_AlertCenter_MatchInfo');
