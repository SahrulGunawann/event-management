<?php


namespace Google\Service\ContainerAnalysis;

class Discovered extends \Google\Model
{
  public $analysisStatus;
  protected $analysisStatusErrorType = Status::class;
  protected $analysisStatusErrorDataType = '';
  public $continuousAnalysis;
  public $lastAnalysisTime;

  public function setAnalysisStatus($analysisStatus)
  {
    $this->analysisStatus = $analysisStatus;
  }
  public function getAnalysisStatus()
  {
    return $this->analysisStatus;
  }
  
  public function setAnalysisStatusError(Status $analysisStatusError)
  {
    $this->analysisStatusError = $analysisStatusError;
  }
  
  public function getAnalysisStatusError()
  {
    return $this->analysisStatusError;
  }
  public function setContinuousAnalysis($continuousAnalysis)
  {
    $this->continuousAnalysis = $continuousAnalysis;
  }
  public function getContinuousAnalysis()
  {
    return $this->continuousAnalysis;
  }
  public function setLastAnalysisTime($lastAnalysisTime)
  {
    $this->lastAnalysisTime = $lastAnalysisTime;
  }
  public function getLastAnalysisTime()
  {
    return $this->lastAnalysisTime;
  }
}


class_alias(Discovered::class, 'Google_Service_ContainerAnalysis_Discovered');
