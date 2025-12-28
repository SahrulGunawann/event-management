<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ProductInputConfig extends \Google\Model
{
  protected $bigQuerySourceType = GoogleCloudRetailV2BigQuerySource::class;
  protected $bigQuerySourceDataType = '';
  protected $gcsSourceType = GoogleCloudRetailV2GcsSource::class;
  protected $gcsSourceDataType = '';
  protected $productInlineSourceType = GoogleCloudRetailV2ProductInlineSource::class;
  protected $productInlineSourceDataType = '';

  
  public function setBigQuerySource(GoogleCloudRetailV2BigQuerySource $bigQuerySource)
  {
    $this->bigQuerySource = $bigQuerySource;
  }
  
  public function getBigQuerySource()
  {
    return $this->bigQuerySource;
  }
  
  public function setGcsSource(GoogleCloudRetailV2GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setProductInlineSource(GoogleCloudRetailV2ProductInlineSource $productInlineSource)
  {
    $this->productInlineSource = $productInlineSource;
  }
  
  public function getProductInlineSource()
  {
    return $this->productInlineSource;
  }
}


class_alias(GoogleCloudRetailV2ProductInputConfig::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ProductInputConfig');
