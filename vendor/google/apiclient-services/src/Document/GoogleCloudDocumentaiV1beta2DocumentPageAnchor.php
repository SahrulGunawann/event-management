<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2DocumentPageAnchor extends \Google\Collection
{
  protected $collection_key = 'pageRefs';
  protected $pageRefsType = GoogleCloudDocumentaiV1beta2DocumentPageAnchorPageRef::class;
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


class_alias(GoogleCloudDocumentaiV1beta2DocumentPageAnchor::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2DocumentPageAnchor');
