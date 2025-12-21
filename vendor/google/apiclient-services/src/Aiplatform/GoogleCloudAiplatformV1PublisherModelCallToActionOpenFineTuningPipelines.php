<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelCallToActionOpenFineTuningPipelines extends \Google\Collection
{
  protected $collection_key = 'fineTuningPipelines';
  protected $fineTuningPipelinesType = GoogleCloudAiplatformV1PublisherModelCallToActionRegionalResourceReferences::class;
  protected $fineTuningPipelinesDataType = 'array';

  
  public function setFineTuningPipelines($fineTuningPipelines)
  {
    $this->fineTuningPipelines = $fineTuningPipelines;
  }
  
  public function getFineTuningPipelines()
  {
    return $this->fineTuningPipelines;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelCallToActionOpenFineTuningPipelines::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelCallToActionOpenFineTuningPipelines');
