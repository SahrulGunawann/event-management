<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2OutputResult extends \Google\Collection
{
  protected $collection_key = 'gcsResult';
  protected $bigqueryResultType = GoogleCloudRetailV2BigQueryOutputResult::class;
  protected $bigqueryResultDataType = 'array';
  protected $gcsResultType = GoogleCloudRetailV2GcsOutputResult::class;
  protected $gcsResultDataType = 'array';

  
  public function setBigqueryResult($bigqueryResult)
  {
    $this->bigqueryResult = $bigqueryResult;
  }
  
  public function getBigqueryResult()
  {
    return $this->bigqueryResult;
  }
  
  public function setGcsResult($gcsResult)
  {
    $this->gcsResult = $gcsResult;
  }
  
  public function getGcsResult()
  {
    return $this->gcsResult;
  }
}


class_alias(GoogleCloudRetailV2OutputResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2OutputResult');
