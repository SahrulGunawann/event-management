<?php


namespace Google\Service\Docs;

class Tab extends \Google\Collection
{
  protected $collection_key = 'childTabs';
  protected $childTabsType = Tab::class;
  protected $childTabsDataType = 'array';
  protected $documentTabType = DocumentTab::class;
  protected $documentTabDataType = '';
  protected $tabPropertiesType = TabProperties::class;
  protected $tabPropertiesDataType = '';

  
  public function setChildTabs($childTabs)
  {
    $this->childTabs = $childTabs;
  }
  
  public function getChildTabs()
  {
    return $this->childTabs;
  }
  
  public function setDocumentTab(DocumentTab $documentTab)
  {
    $this->documentTab = $documentTab;
  }
  
  public function getDocumentTab()
  {
    return $this->documentTab;
  }
  
  public function setTabProperties(TabProperties $tabProperties)
  {
    $this->tabProperties = $tabProperties;
  }
  
  public function getTabProperties()
  {
    return $this->tabProperties;
  }
}


class_alias(Tab::class, 'Google_Service_Docs_Tab');
