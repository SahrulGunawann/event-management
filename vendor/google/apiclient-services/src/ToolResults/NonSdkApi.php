<?php


namespace Google\Service\ToolResults;

class NonSdkApi extends \Google\Collection
{
  public const LIST_NONE = 'NONE';
  public const LIST_WHITE = 'WHITE';
  public const LIST_BLACK = 'BLACK';
  public const LIST_GREY = 'GREY';
  public const LIST_GREY_MAX_O = 'GREY_MAX_O';
  public const LIST_GREY_MAX_P = 'GREY_MAX_P';
  public const LIST_GREY_MAX_Q = 'GREY_MAX_Q';
  public const LIST_GREY_MAX_R = 'GREY_MAX_R';
  public const LIST_GREY_MAX_S = 'GREY_MAX_S';
  protected $collection_key = 'insights';
  
  public $apiSignature;
  
  public $exampleStackTraces;
  protected $insightsType = NonSdkApiInsight::class;
  protected $insightsDataType = 'array';
  
  public $invocationCount;
  
  public $list;

  
  public function setApiSignature($apiSignature)
  {
    $this->apiSignature = $apiSignature;
  }
  
  public function getApiSignature()
  {
    return $this->apiSignature;
  }
  
  public function setExampleStackTraces($exampleStackTraces)
  {
    $this->exampleStackTraces = $exampleStackTraces;
  }
  
  public function getExampleStackTraces()
  {
    return $this->exampleStackTraces;
  }
  
  public function setInsights($insights)
  {
    $this->insights = $insights;
  }
  
  public function getInsights()
  {
    return $this->insights;
  }
  
  public function setInvocationCount($invocationCount)
  {
    $this->invocationCount = $invocationCount;
  }
  
  public function getInvocationCount()
  {
    return $this->invocationCount;
  }
  
  public function setList($list)
  {
    $this->list = $list;
  }
  
  public function getList()
  {
    return $this->list;
  }
}


class_alias(NonSdkApi::class, 'Google_Service_ToolResults_NonSdkApi');
