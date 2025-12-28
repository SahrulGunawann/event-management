<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1Event extends \Google\Collection
{
  
  public const FRAUD_PREVENTION_FRAUD_PREVENTION_UNSPECIFIED = 'FRAUD_PREVENTION_UNSPECIFIED';
  
  public const FRAUD_PREVENTION_ENABLED = 'ENABLED';
  
  public const FRAUD_PREVENTION_DISABLED = 'DISABLED';
  protected $collection_key = 'headers';
  
  public $expectedAction;
  
  public $express;
  
  public $firewallPolicyEvaluation;
  
  public $fraudPrevention;
  
  public $hashedAccountId;
  
  public $headers;
  
  public $ja3;
  
  public $ja4;
  
  public $requestedUri;
  
  public $siteKey;
  
  public $token;
  protected $transactionDataType = GoogleCloudRecaptchaenterpriseV1TransactionData::class;
  protected $transactionDataDataType = '';
  
  public $userAgent;
  protected $userInfoType = GoogleCloudRecaptchaenterpriseV1UserInfo::class;
  protected $userInfoDataType = '';
  
  public $userIpAddress;
  
  public $wafTokenAssessment;

  
  public function setExpectedAction($expectedAction)
  {
    $this->expectedAction = $expectedAction;
  }
  
  public function getExpectedAction()
  {
    return $this->expectedAction;
  }
  
  public function setExpress($express)
  {
    $this->express = $express;
  }
  
  public function getExpress()
  {
    return $this->express;
  }
  
  public function setFirewallPolicyEvaluation($firewallPolicyEvaluation)
  {
    $this->firewallPolicyEvaluation = $firewallPolicyEvaluation;
  }
  
  public function getFirewallPolicyEvaluation()
  {
    return $this->firewallPolicyEvaluation;
  }
  
  public function setFraudPrevention($fraudPrevention)
  {
    $this->fraudPrevention = $fraudPrevention;
  }
  
  public function getFraudPrevention()
  {
    return $this->fraudPrevention;
  }
  
  public function setHashedAccountId($hashedAccountId)
  {
    $this->hashedAccountId = $hashedAccountId;
  }
  
  public function getHashedAccountId()
  {
    return $this->hashedAccountId;
  }
  
  public function setHeaders($headers)
  {
    $this->headers = $headers;
  }
  
  public function getHeaders()
  {
    return $this->headers;
  }
  
  public function setJa3($ja3)
  {
    $this->ja3 = $ja3;
  }
  
  public function getJa3()
  {
    return $this->ja3;
  }
  
  public function setJa4($ja4)
  {
    $this->ja4 = $ja4;
  }
  
  public function getJa4()
  {
    return $this->ja4;
  }
  
  public function setRequestedUri($requestedUri)
  {
    $this->requestedUri = $requestedUri;
  }
  
  public function getRequestedUri()
  {
    return $this->requestedUri;
  }
  
  public function setSiteKey($siteKey)
  {
    $this->siteKey = $siteKey;
  }
  
  public function getSiteKey()
  {
    return $this->siteKey;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setTransactionData(GoogleCloudRecaptchaenterpriseV1TransactionData $transactionData)
  {
    $this->transactionData = $transactionData;
  }
  
  public function getTransactionData()
  {
    return $this->transactionData;
  }
  
  public function setUserAgent($userAgent)
  {
    $this->userAgent = $userAgent;
  }
  
  public function getUserAgent()
  {
    return $this->userAgent;
  }
  
  public function setUserInfo(GoogleCloudRecaptchaenterpriseV1UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
  
  public function setUserIpAddress($userIpAddress)
  {
    $this->userIpAddress = $userIpAddress;
  }
  
  public function getUserIpAddress()
  {
    return $this->userIpAddress;
  }
  
  public function setWafTokenAssessment($wafTokenAssessment)
  {
    $this->wafTokenAssessment = $wafTokenAssessment;
  }
  
  public function getWafTokenAssessment()
  {
    return $this->wafTokenAssessment;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1Event::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1Event');
