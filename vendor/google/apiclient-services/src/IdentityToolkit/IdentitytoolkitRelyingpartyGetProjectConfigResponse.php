<?php


namespace Google\Service\IdentityToolkit;

class IdentitytoolkitRelyingpartyGetProjectConfigResponse extends \Google\Collection
{
  protected $collection_key = 'idpConfig';
  
  public $allowPasswordUser;
  
  public $apiKey;
  
  public $authorizedDomains;
  protected $changeEmailTemplateType = EmailTemplate::class;
  protected $changeEmailTemplateDataType = '';
  
  public $dynamicLinksDomain;
  
  public $enableAnonymousUser;
  protected $idpConfigType = IdpConfig::class;
  protected $idpConfigDataType = 'array';
  protected $legacyResetPasswordTemplateType = EmailTemplate::class;
  protected $legacyResetPasswordTemplateDataType = '';
  
  public $projectId;
  protected $resetPasswordTemplateType = EmailTemplate::class;
  protected $resetPasswordTemplateDataType = '';
  
  public $useEmailSending;
  protected $verifyEmailTemplateType = EmailTemplate::class;
  protected $verifyEmailTemplateDataType = '';

  
  public function setAllowPasswordUser($allowPasswordUser)
  {
    $this->allowPasswordUser = $allowPasswordUser;
  }
  
  public function getAllowPasswordUser()
  {
    return $this->allowPasswordUser;
  }
  
  public function setApiKey($apiKey)
  {
    $this->apiKey = $apiKey;
  }
  
  public function getApiKey()
  {
    return $this->apiKey;
  }
  
  public function setAuthorizedDomains($authorizedDomains)
  {
    $this->authorizedDomains = $authorizedDomains;
  }
  
  public function getAuthorizedDomains()
  {
    return $this->authorizedDomains;
  }
  
  public function setChangeEmailTemplate(EmailTemplate $changeEmailTemplate)
  {
    $this->changeEmailTemplate = $changeEmailTemplate;
  }
  
  public function getChangeEmailTemplate()
  {
    return $this->changeEmailTemplate;
  }
  
  public function setDynamicLinksDomain($dynamicLinksDomain)
  {
    $this->dynamicLinksDomain = $dynamicLinksDomain;
  }
  
  public function getDynamicLinksDomain()
  {
    return $this->dynamicLinksDomain;
  }
  
  public function setEnableAnonymousUser($enableAnonymousUser)
  {
    $this->enableAnonymousUser = $enableAnonymousUser;
  }
  
  public function getEnableAnonymousUser()
  {
    return $this->enableAnonymousUser;
  }
  
  public function setIdpConfig($idpConfig)
  {
    $this->idpConfig = $idpConfig;
  }
  
  public function getIdpConfig()
  {
    return $this->idpConfig;
  }
  
  public function setLegacyResetPasswordTemplate(EmailTemplate $legacyResetPasswordTemplate)
  {
    $this->legacyResetPasswordTemplate = $legacyResetPasswordTemplate;
  }
  
  public function getLegacyResetPasswordTemplate()
  {
    return $this->legacyResetPasswordTemplate;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setResetPasswordTemplate(EmailTemplate $resetPasswordTemplate)
  {
    $this->resetPasswordTemplate = $resetPasswordTemplate;
  }
  
  public function getResetPasswordTemplate()
  {
    return $this->resetPasswordTemplate;
  }
  
  public function setUseEmailSending($useEmailSending)
  {
    $this->useEmailSending = $useEmailSending;
  }
  
  public function getUseEmailSending()
  {
    return $this->useEmailSending;
  }
  
  public function setVerifyEmailTemplate(EmailTemplate $verifyEmailTemplate)
  {
    $this->verifyEmailTemplate = $verifyEmailTemplate;
  }
  
  public function getVerifyEmailTemplate()
  {
    return $this->verifyEmailTemplate;
  }
}


class_alias(IdentitytoolkitRelyingpartyGetProjectConfigResponse::class, 'Google_Service_IdentityToolkit_IdentitytoolkitRelyingpartyGetProjectConfigResponse');
