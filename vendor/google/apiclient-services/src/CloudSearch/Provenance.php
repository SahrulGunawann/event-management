<?php


namespace Google\Service\CloudSearch;

class Provenance extends \Google\Collection
{
  protected $collection_key = 'itemtype';
  
  public $annotationBlob;
  
  public $canonicalUrl;
  
  public $inputUrl;
  
  public $itemtype;
  
  public $retrievedTimestampMsec;
  
  public $retrievedUrl;

  
  public function setAnnotationBlob($annotationBlob)
  {
    $this->annotationBlob = $annotationBlob;
  }
  
  public function getAnnotationBlob()
  {
    return $this->annotationBlob;
  }
  
  public function setCanonicalUrl($canonicalUrl)
  {
    $this->canonicalUrl = $canonicalUrl;
  }
  
  public function getCanonicalUrl()
  {
    return $this->canonicalUrl;
  }
  
  public function setInputUrl($inputUrl)
  {
    $this->inputUrl = $inputUrl;
  }
  
  public function getInputUrl()
  {
    return $this->inputUrl;
  }
  
  public function setItemtype($itemtype)
  {
    $this->itemtype = $itemtype;
  }
  
  public function getItemtype()
  {
    return $this->itemtype;
  }
  
  public function setRetrievedTimestampMsec($retrievedTimestampMsec)
  {
    $this->retrievedTimestampMsec = $retrievedTimestampMsec;
  }
  
  public function getRetrievedTimestampMsec()
  {
    return $this->retrievedTimestampMsec;
  }
  
  public function setRetrievedUrl($retrievedUrl)
  {
    $this->retrievedUrl = $retrievedUrl;
  }
  
  public function getRetrievedUrl()
  {
    return $this->retrievedUrl;
  }
}


class_alias(Provenance::class, 'Google_Service_CloudSearch_Provenance');
