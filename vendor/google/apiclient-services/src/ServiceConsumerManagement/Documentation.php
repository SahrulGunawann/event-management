<?php


namespace Google\Service\ServiceConsumerManagement;

class Documentation extends \Google\Collection
{
  protected $collection_key = 'sectionOverrides';
  
  public $additionalIamInfo;
  
  public $documentationRootUrl;
  
  public $overview;
  protected $pagesType = Page::class;
  protected $pagesDataType = 'array';
  protected $rulesType = DocumentationRule::class;
  protected $rulesDataType = 'array';
  protected $sectionOverridesType = Page::class;
  protected $sectionOverridesDataType = 'array';
  
  public $serviceRootUrl;
  
  public $summary;

  
  public function setAdditionalIamInfo($additionalIamInfo)
  {
    $this->additionalIamInfo = $additionalIamInfo;
  }
  
  public function getAdditionalIamInfo()
  {
    return $this->additionalIamInfo;
  }
  
  public function setDocumentationRootUrl($documentationRootUrl)
  {
    $this->documentationRootUrl = $documentationRootUrl;
  }
  
  public function getDocumentationRootUrl()
  {
    return $this->documentationRootUrl;
  }
  
  public function setOverview($overview)
  {
    $this->overview = $overview;
  }
  
  public function getOverview()
  {
    return $this->overview;
  }
  
  public function setPages($pages)
  {
    $this->pages = $pages;
  }
  
  public function getPages()
  {
    return $this->pages;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setSectionOverrides($sectionOverrides)
  {
    $this->sectionOverrides = $sectionOverrides;
  }
  
  public function getSectionOverrides()
  {
    return $this->sectionOverrides;
  }
  
  public function setServiceRootUrl($serviceRootUrl)
  {
    $this->serviceRootUrl = $serviceRootUrl;
  }
  
  public function getServiceRootUrl()
  {
    return $this->serviceRootUrl;
  }
  
  public function setSummary($summary)
  {
    $this->summary = $summary;
  }
  
  public function getSummary()
  {
    return $this->summary;
  }
}


class_alias(Documentation::class, 'Google_Service_ServiceConsumerManagement_Documentation');
