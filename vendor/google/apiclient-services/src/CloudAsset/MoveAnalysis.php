<?php


namespace Google\Service\CloudAsset;

class MoveAnalysis extends \Google\Model
{
  protected $analysisType = MoveAnalysisResult::class;
  protected $analysisDataType = '';
  
  public $displayName;
  protected $errorType = Status::class;
  protected $errorDataType = '';

  
  public function setAnalysis(MoveAnalysisResult $analysis)
  {
    $this->analysis = $analysis;
  }
  
  public function getAnalysis()
  {
    return $this->analysis;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
}


class_alias(MoveAnalysis::class, 'Google_Service_CloudAsset_MoveAnalysis');
