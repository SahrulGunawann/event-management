<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1FirewallAction extends \Google\Model
{
  protected $allowType = GoogleCloudRecaptchaenterpriseV1FirewallActionAllowAction::class;
  protected $allowDataType = '';
  protected $blockType = GoogleCloudRecaptchaenterpriseV1FirewallActionBlockAction::class;
  protected $blockDataType = '';
  protected $includeRecaptchaScriptType = GoogleCloudRecaptchaenterpriseV1FirewallActionIncludeRecaptchaScriptAction::class;
  protected $includeRecaptchaScriptDataType = '';
  protected $redirectType = GoogleCloudRecaptchaenterpriseV1FirewallActionRedirectAction::class;
  protected $redirectDataType = '';
  protected $setHeaderType = GoogleCloudRecaptchaenterpriseV1FirewallActionSetHeaderAction::class;
  protected $setHeaderDataType = '';
  protected $substituteType = GoogleCloudRecaptchaenterpriseV1FirewallActionSubstituteAction::class;
  protected $substituteDataType = '';

  
  public function setAllow(GoogleCloudRecaptchaenterpriseV1FirewallActionAllowAction $allow)
  {
    $this->allow = $allow;
  }
  
  public function getAllow()
  {
    return $this->allow;
  }
  
  public function setBlock(GoogleCloudRecaptchaenterpriseV1FirewallActionBlockAction $block)
  {
    $this->block = $block;
  }
  
  public function getBlock()
  {
    return $this->block;
  }
  
  public function setIncludeRecaptchaScript(GoogleCloudRecaptchaenterpriseV1FirewallActionIncludeRecaptchaScriptAction $includeRecaptchaScript)
  {
    $this->includeRecaptchaScript = $includeRecaptchaScript;
  }
  
  public function getIncludeRecaptchaScript()
  {
    return $this->includeRecaptchaScript;
  }
  
  public function setRedirect(GoogleCloudRecaptchaenterpriseV1FirewallActionRedirectAction $redirect)
  {
    $this->redirect = $redirect;
  }
  
  public function getRedirect()
  {
    return $this->redirect;
  }
  
  public function setSetHeader(GoogleCloudRecaptchaenterpriseV1FirewallActionSetHeaderAction $setHeader)
  {
    $this->setHeader = $setHeader;
  }
  
  public function getSetHeader()
  {
    return $this->setHeader;
  }
  
  public function setSubstitute(GoogleCloudRecaptchaenterpriseV1FirewallActionSubstituteAction $substitute)
  {
    $this->substitute = $substitute;
  }
  
  public function getSubstitute()
  {
    return $this->substitute;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1FirewallAction::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1FirewallAction');
