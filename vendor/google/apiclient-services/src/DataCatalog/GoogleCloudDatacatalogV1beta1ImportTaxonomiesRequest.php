<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1ImportTaxonomiesRequest extends \Google\Model
{
  protected $inlineSourceType = GoogleCloudDatacatalogV1beta1InlineSource::class;
  protected $inlineSourceDataType = '';

  
  public function setInlineSource(GoogleCloudDatacatalogV1beta1InlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1ImportTaxonomiesRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1ImportTaxonomiesRequest');
