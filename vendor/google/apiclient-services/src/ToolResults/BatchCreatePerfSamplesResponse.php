<?php


namespace Google\Service\ToolResults;

class BatchCreatePerfSamplesResponse extends \Google\Collection
{
  protected $collection_key = 'perfSamples';
  protected $perfSamplesType = PerfSample::class;
  protected $perfSamplesDataType = 'array';

  
  public function setPerfSamples($perfSamples)
  {
    $this->perfSamples = $perfSamples;
  }
  
  public function getPerfSamples()
  {
    return $this->perfSamples;
  }
}


class_alias(BatchCreatePerfSamplesResponse::class, 'Google_Service_ToolResults_BatchCreatePerfSamplesResponse');
