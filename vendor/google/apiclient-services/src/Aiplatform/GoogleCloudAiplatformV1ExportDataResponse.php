<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportDataResponse extends \Google\Collection
{
  protected $collection_key = 'exportedFiles';
  protected $dataStatsType = GoogleCloudAiplatformV1ModelDataStats::class;
  protected $dataStatsDataType = '';
  
  public $exportedFiles;

  
  public function setDataStats(GoogleCloudAiplatformV1ModelDataStats $dataStats)
  {
    $this->dataStats = $dataStats;
  }
  
  public function getDataStats()
  {
    return $this->dataStats;
  }
  
  public function setExportedFiles($exportedFiles)
  {
    $this->exportedFiles = $exportedFiles;
  }
  
  public function getExportedFiles()
  {
    return $this->exportedFiles;
  }
}


class_alias(GoogleCloudAiplatformV1ExportDataResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportDataResponse');
