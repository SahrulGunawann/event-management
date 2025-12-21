<?php


namespace Google\Service\ToolResults;

class BatchCreatePerfSamplesRequest extends \Google\Collection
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


class_alias(BatchCreatePerfSamplesRequest::class, 'Google_Service_ToolResults_BatchCreatePerfSamplesRequest');
