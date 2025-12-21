<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSExampleSet extends \Google\Model
{
  protected $fileSpecType = XPSFileSpec::class;
  protected $fileSpecDataType = '';
  
  public $fingerprint;
  
  public $numExamples;
  
  public $numInputSources;

  
  public function setFileSpec(XPSFileSpec $fileSpec)
  {
    $this->fileSpec = $fileSpec;
  }
  
  public function getFileSpec()
  {
    return $this->fileSpec;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setNumExamples($numExamples)
  {
    $this->numExamples = $numExamples;
  }
  
  public function getNumExamples()
  {
    return $this->numExamples;
  }
  
  public function setNumInputSources($numInputSources)
  {
    $this->numInputSources = $numInputSources;
  }
  
  public function getNumInputSources()
  {
    return $this->numInputSources;
  }
}


class_alias(XPSExampleSet::class, 'Google_Service_CloudNaturalLanguage_XPSExampleSet');
