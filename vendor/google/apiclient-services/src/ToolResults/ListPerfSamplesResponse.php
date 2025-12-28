<?php


namespace Google\Service\ToolResults;

class ListPerfSamplesResponse extends \Google\Collection
{
  protected $collection_key = 'perfSamples';
  
  public $nextPageToken;
  protected $perfSamplesType = PerfSample::class;
  protected $perfSamplesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPerfSamples($perfSamples)
  {
    $this->perfSamples = $perfSamples;
  }
  
  public function getPerfSamples()
  {
    return $this->perfSamples;
  }
}


class_alias(ListPerfSamplesResponse::class, 'Google_Service_ToolResults_ListPerfSamplesResponse');
