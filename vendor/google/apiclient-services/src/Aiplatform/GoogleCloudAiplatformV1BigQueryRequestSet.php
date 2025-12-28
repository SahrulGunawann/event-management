<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BigQueryRequestSet extends \Google\Model
{
  
  public $candidateResponseColumns;
  
  public $promptColumn;
  
  public $rubricsColumn;
  protected $samplingConfigType = GoogleCloudAiplatformV1BigQueryRequestSetSamplingConfig::class;
  protected $samplingConfigDataType = '';
  
  public $uri;

  
  public function setCandidateResponseColumns($candidateResponseColumns)
  {
    $this->candidateResponseColumns = $candidateResponseColumns;
  }
  
  public function getCandidateResponseColumns()
  {
    return $this->candidateResponseColumns;
  }
  
  public function setPromptColumn($promptColumn)
  {
    $this->promptColumn = $promptColumn;
  }
  
  public function getPromptColumn()
  {
    return $this->promptColumn;
  }
  
  public function setRubricsColumn($rubricsColumn)
  {
    $this->rubricsColumn = $rubricsColumn;
  }
  
  public function getRubricsColumn()
  {
    return $this->rubricsColumn;
  }
  
  public function setSamplingConfig(GoogleCloudAiplatformV1BigQueryRequestSetSamplingConfig $samplingConfig)
  {
    $this->samplingConfig = $samplingConfig;
  }
  
  public function getSamplingConfig()
  {
    return $this->samplingConfig;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudAiplatformV1BigQueryRequestSet::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BigQueryRequestSet');
