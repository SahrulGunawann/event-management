<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ProcessOptionsIndividualPageSelector extends \Google\Collection
{
  protected $collection_key = 'pages';
  
  public $pages;

  
  public function setPages($pages)
  {
    $this->pages = $pages;
  }
  
  public function getPages()
  {
    return $this->pages;
  }
}


class_alias(GoogleCloudDocumentaiV1ProcessOptionsIndividualPageSelector::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ProcessOptionsIndividualPageSelector');
