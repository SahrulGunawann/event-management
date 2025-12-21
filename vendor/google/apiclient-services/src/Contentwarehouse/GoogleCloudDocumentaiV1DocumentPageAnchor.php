<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1DocumentPageAnchor extends \Google\Collection
{
  protected $collection_key = 'pageRefs';
  protected $pageRefsType = GoogleCloudDocumentaiV1DocumentPageAnchorPageRef::class;
  protected $pageRefsDataType = 'array';

  
  public function setPageRefs($pageRefs)
  {
    $this->pageRefs = $pageRefs;
  }
  
  public function getPageRefs()
  {
    return $this->pageRefs;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentPageAnchor::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1DocumentPageAnchor');
