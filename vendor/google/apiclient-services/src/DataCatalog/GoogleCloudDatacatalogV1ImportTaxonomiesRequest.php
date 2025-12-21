<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ImportTaxonomiesRequest extends \Google\Model
{
  protected $crossRegionalSourceType = GoogleCloudDatacatalogV1CrossRegionalSource::class;
  protected $crossRegionalSourceDataType = '';
  protected $inlineSourceType = GoogleCloudDatacatalogV1InlineSource::class;
  protected $inlineSourceDataType = '';

  
  public function setCrossRegionalSource(GoogleCloudDatacatalogV1CrossRegionalSource $crossRegionalSource)
  {
    $this->crossRegionalSource = $crossRegionalSource;
  }
  
  public function getCrossRegionalSource()
  {
    return $this->crossRegionalSource;
  }
  
  public function setInlineSource(GoogleCloudDatacatalogV1InlineSource $inlineSource)
  {
    $this->inlineSource = $inlineSource;
  }
  
  public function getInlineSource()
  {
    return $this->inlineSource;
  }
}


class_alias(GoogleCloudDatacatalogV1ImportTaxonomiesRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ImportTaxonomiesRequest');
