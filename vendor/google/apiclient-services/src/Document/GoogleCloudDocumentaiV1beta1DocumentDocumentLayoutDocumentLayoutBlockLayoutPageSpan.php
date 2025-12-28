<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutPageSpan extends \Google\Model
{
  
  public $pageEnd;
  
  public $pageStart;

  
  public function setPageEnd($pageEnd)
  {
    $this->pageEnd = $pageEnd;
  }
  
  public function getPageEnd()
  {
    return $this->pageEnd;
  }
  
  public function setPageStart($pageStart)
  {
    $this->pageStart = $pageStart;
  }
  
  public function getPageStart()
  {
    return $this->pageStart;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutPageSpan::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentDocumentLayoutDocumentLayoutBlockLayoutPageSpan');
