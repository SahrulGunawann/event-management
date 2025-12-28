<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1FilesetSpec extends \Google\Model
{
  protected $dataplexFilesetType = GoogleCloudDatacatalogV1DataplexFilesetSpec::class;
  protected $dataplexFilesetDataType = '';

  
  public function setDataplexFileset(GoogleCloudDatacatalogV1DataplexFilesetSpec $dataplexFileset)
  {
    $this->dataplexFileset = $dataplexFileset;
  }
  
  public function getDataplexFileset()
  {
    return $this->dataplexFileset;
  }
}


class_alias(GoogleCloudDatacatalogV1FilesetSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1FilesetSpec');
