<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImportRagFilesConfig extends \Google\Model
{
  protected $gcsSourceType = GoogleCloudAiplatformV1GcsSource::class;
  protected $gcsSourceDataType = '';
  protected $googleDriveSourceType = GoogleCloudAiplatformV1GoogleDriveSource::class;
  protected $googleDriveSourceDataType = '';
  protected $importResultBigquerySinkType = GoogleCloudAiplatformV1BigQueryDestination::class;
  protected $importResultBigquerySinkDataType = '';
  protected $importResultGcsSinkType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $importResultGcsSinkDataType = '';
  protected $jiraSourceType = GoogleCloudAiplatformV1JiraSource::class;
  protected $jiraSourceDataType = '';
  
  public $maxEmbeddingRequestsPerMin;
  protected $partialFailureBigquerySinkType = GoogleCloudAiplatformV1BigQueryDestination::class;
  protected $partialFailureBigquerySinkDataType = '';
  protected $partialFailureGcsSinkType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $partialFailureGcsSinkDataType = '';
  protected $ragFileParsingConfigType = GoogleCloudAiplatformV1RagFileParsingConfig::class;
  protected $ragFileParsingConfigDataType = '';
  protected $ragFileTransformationConfigType = GoogleCloudAiplatformV1RagFileTransformationConfig::class;
  protected $ragFileTransformationConfigDataType = '';
  
  public $rebuildAnnIndex;
  protected $sharePointSourcesType = GoogleCloudAiplatformV1SharePointSources::class;
  protected $sharePointSourcesDataType = '';
  protected $slackSourceType = GoogleCloudAiplatformV1SlackSource::class;
  protected $slackSourceDataType = '';

  
  public function setGcsSource(GoogleCloudAiplatformV1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setGoogleDriveSource(GoogleCloudAiplatformV1GoogleDriveSource $googleDriveSource)
  {
    $this->googleDriveSource = $googleDriveSource;
  }
  
  public function getGoogleDriveSource()
  {
    return $this->googleDriveSource;
  }
  
  public function setImportResultBigquerySink(GoogleCloudAiplatformV1BigQueryDestination $importResultBigquerySink)
  {
    $this->importResultBigquerySink = $importResultBigquerySink;
  }
  
  public function getImportResultBigquerySink()
  {
    return $this->importResultBigquerySink;
  }
  
  public function setImportResultGcsSink(GoogleCloudAiplatformV1GcsDestination $importResultGcsSink)
  {
    $this->importResultGcsSink = $importResultGcsSink;
  }
  
  public function getImportResultGcsSink()
  {
    return $this->importResultGcsSink;
  }
  
  public function setJiraSource(GoogleCloudAiplatformV1JiraSource $jiraSource)
  {
    $this->jiraSource = $jiraSource;
  }
  
  public function getJiraSource()
  {
    return $this->jiraSource;
  }
  
  public function setMaxEmbeddingRequestsPerMin($maxEmbeddingRequestsPerMin)
  {
    $this->maxEmbeddingRequestsPerMin = $maxEmbeddingRequestsPerMin;
  }
  
  public function getMaxEmbeddingRequestsPerMin()
  {
    return $this->maxEmbeddingRequestsPerMin;
  }
  
  public function setPartialFailureBigquerySink(GoogleCloudAiplatformV1BigQueryDestination $partialFailureBigquerySink)
  {
    $this->partialFailureBigquerySink = $partialFailureBigquerySink;
  }
  
  public function getPartialFailureBigquerySink()
  {
    return $this->partialFailureBigquerySink;
  }
  
  public function setPartialFailureGcsSink(GoogleCloudAiplatformV1GcsDestination $partialFailureGcsSink)
  {
    $this->partialFailureGcsSink = $partialFailureGcsSink;
  }
  
  public function getPartialFailureGcsSink()
  {
    return $this->partialFailureGcsSink;
  }
  
  public function setRagFileParsingConfig(GoogleCloudAiplatformV1RagFileParsingConfig $ragFileParsingConfig)
  {
    $this->ragFileParsingConfig = $ragFileParsingConfig;
  }
  
  public function getRagFileParsingConfig()
  {
    return $this->ragFileParsingConfig;
  }
  
  public function setRagFileTransformationConfig(GoogleCloudAiplatformV1RagFileTransformationConfig $ragFileTransformationConfig)
  {
    $this->ragFileTransformationConfig = $ragFileTransformationConfig;
  }
  
  public function getRagFileTransformationConfig()
  {
    return $this->ragFileTransformationConfig;
  }
  
  public function setRebuildAnnIndex($rebuildAnnIndex)
  {
    $this->rebuildAnnIndex = $rebuildAnnIndex;
  }
  
  public function getRebuildAnnIndex()
  {
    return $this->rebuildAnnIndex;
  }
  
  public function setSharePointSources(GoogleCloudAiplatformV1SharePointSources $sharePointSources)
  {
    $this->sharePointSources = $sharePointSources;
  }
  
  public function getSharePointSources()
  {
    return $this->sharePointSources;
  }
  
  public function setSlackSource(GoogleCloudAiplatformV1SlackSource $slackSource)
  {
    $this->slackSource = $slackSource;
  }
  
  public function getSlackSource()
  {
    return $this->slackSource;
  }
}


class_alias(GoogleCloudAiplatformV1ImportRagFilesConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImportRagFilesConfig');
