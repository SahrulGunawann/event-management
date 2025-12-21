<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeAddOnEntryPoint extends \Google\Model
{
  
  public const ADD_ON_TYPE_UNKNOWN_ADDON_TYPE = 'UNKNOWN_ADDON_TYPE';
  
  public const ADD_ON_TYPE_GMAIL = 'GMAIL';
  
  public const ADD_ON_TYPE_DATA_STUDIO = 'DATA_STUDIO';
  
  public $addOnType;
  
  public $description;
  
  public $helpUrl;
  
  public $postInstallTipUrl;
  
  public $reportIssueUrl;
  
  public $title;

  
  public function setAddOnType($addOnType)
  {
    $this->addOnType = $addOnType;
  }
  
  public function getAddOnType()
  {
    return $this->addOnType;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setHelpUrl($helpUrl)
  {
    $this->helpUrl = $helpUrl;
  }
  
  public function getHelpUrl()
  {
    return $this->helpUrl;
  }
  
  public function setPostInstallTipUrl($postInstallTipUrl)
  {
    $this->postInstallTipUrl = $postInstallTipUrl;
  }
  
  public function getPostInstallTipUrl()
  {
    return $this->postInstallTipUrl;
  }
  
  public function setReportIssueUrl($reportIssueUrl)
  {
    $this->reportIssueUrl = $reportIssueUrl;
  }
  
  public function getReportIssueUrl()
  {
    return $this->reportIssueUrl;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleAppsScriptTypeAddOnEntryPoint::class, 'Google_Service_Script_GoogleAppsScriptTypeAddOnEntryPoint');
