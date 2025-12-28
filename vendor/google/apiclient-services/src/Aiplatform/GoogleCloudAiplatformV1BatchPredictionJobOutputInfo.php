<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchPredictionJobOutputInfo extends \Google\Model
{
  
  public $bigqueryOutputDataset;
  
  public $bigqueryOutputTable;
  
  public $gcsOutputDirectory;

  
  public function setBigqueryOutputDataset($bigqueryOutputDataset)
  {
    $this->bigqueryOutputDataset = $bigqueryOutputDataset;
  }
  
  public function getBigqueryOutputDataset()
  {
    return $this->bigqueryOutputDataset;
  }
  
  public function setBigqueryOutputTable($bigqueryOutputTable)
  {
    $this->bigqueryOutputTable = $bigqueryOutputTable;
  }
  
  public function getBigqueryOutputTable()
  {
    return $this->bigqueryOutputTable;
  }
  
  public function setGcsOutputDirectory($gcsOutputDirectory)
  {
    $this->gcsOutputDirectory = $gcsOutputDirectory;
  }
  
  public function getGcsOutputDirectory()
  {
    return $this->gcsOutputDirectory;
  }
}


class_alias(GoogleCloudAiplatformV1BatchPredictionJobOutputInfo::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchPredictionJobOutputInfo');
