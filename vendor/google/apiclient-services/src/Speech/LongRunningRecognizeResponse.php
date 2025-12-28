<?php


namespace Google\Service\Speech;

class LongRunningRecognizeResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  protected $outputConfigType = TranscriptOutputConfig::class;
  protected $outputConfigDataType = '';
  protected $outputErrorType = Status::class;
  protected $outputErrorDataType = '';
  
  public $requestId;
  protected $resultsType = SpeechRecognitionResult::class;
  protected $resultsDataType = 'array';
  protected $speechAdaptationInfoType = SpeechAdaptationInfo::class;
  protected $speechAdaptationInfoDataType = '';
  
  public $totalBilledTime;

  
  public function setOutputConfig(TranscriptOutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
  
  public function setOutputError(Status $outputError)
  {
    $this->outputError = $outputError;
  }
  
  public function getOutputError()
  {
    return $this->outputError;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setSpeechAdaptationInfo(SpeechAdaptationInfo $speechAdaptationInfo)
  {
    $this->speechAdaptationInfo = $speechAdaptationInfo;
  }
  
  public function getSpeechAdaptationInfo()
  {
    return $this->speechAdaptationInfo;
  }
  
  public function setTotalBilledTime($totalBilledTime)
  {
    $this->totalBilledTime = $totalBilledTime;
  }
  
  public function getTotalBilledTime()
  {
    return $this->totalBilledTime;
  }
}


class_alias(LongRunningRecognizeResponse::class, 'Google_Service_Speech_LongRunningRecognizeResponse');
