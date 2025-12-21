<?php


namespace Google\Service\Speech;

class RecognizeResponse extends \Google\Collection
{
  protected $collection_key = 'results';
  
  public $requestId;
  protected $resultsType = SpeechRecognitionResult::class;
  protected $resultsDataType = 'array';
  protected $speechAdaptationInfoType = SpeechAdaptationInfo::class;
  protected $speechAdaptationInfoDataType = '';
  
  public $totalBilledTime;
  
  public $usingLegacyModels;

  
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
  
  public function setUsingLegacyModels($usingLegacyModels)
  {
    $this->usingLegacyModels = $usingLegacyModels;
  }
  
  public function getUsingLegacyModels()
  {
    return $this->usingLegacyModels;
  }
}


class_alias(RecognizeResponse::class, 'Google_Service_Speech_RecognizeResponse');
