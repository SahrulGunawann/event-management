<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1DataplexFilesetSpec extends \Google\Model
{
  protected $dataplexSpecType = GoogleCloudDatacatalogV1DataplexSpec::class;
  protected $dataplexSpecDataType = '';

  
  public function setDataplexSpec(GoogleCloudDatacatalogV1DataplexSpec $dataplexSpec)
  {
    $this->dataplexSpec = $dataplexSpec;
  }
  
  public function getDataplexSpec()
  {
    return $this->dataplexSpec;
  }
}


class_alias(GoogleCloudDatacatalogV1DataplexFilesetSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1DataplexFilesetSpec');
