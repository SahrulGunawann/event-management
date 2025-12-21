<?php


namespace Google\Service\AnalyticsReporting;

class PageviewData extends \Google\Model
{
  
  public $pagePath;
  
  public $pageTitle;

  
  public function setPagePath($pagePath)
  {
    $this->pagePath = $pagePath;
  }
  
  public function getPagePath()
  {
    return $this->pagePath;
  }
  
  public function setPageTitle($pageTitle)
  {
    $this->pageTitle = $pageTitle;
  }
  
  public function getPageTitle()
  {
    return $this->pageTitle;
  }
}


class_alias(PageviewData::class, 'Google_Service_AnalyticsReporting_PageviewData');
