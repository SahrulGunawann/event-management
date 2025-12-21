<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentPageAnchor extends \Google\Collection
{
  protected $collection_key = 'pageRefs';
  protected $pageRefsType = GoogleCloudDocumentaiV1beta1DocumentPageAnchorPageRef::class;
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


class_alias(GoogleCloudDocumentaiV1beta1DocumentPageAnchor::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentPageAnchor');
