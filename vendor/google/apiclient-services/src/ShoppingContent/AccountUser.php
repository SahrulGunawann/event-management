<?php


namespace Google\Service\ShoppingContent;

class AccountUser extends \Google\Model
{
  
  public $admin;
  
  public $emailAddress;
  
  public $orderManager;
  
  public $paymentsAnalyst;
  
  public $paymentsManager;
  
  public $readOnly;
  
  public $reportingManager;

  
  public function setAdmin($admin)
  {
    $this->admin = $admin;
  }
  
  public function getAdmin()
  {
    return $this->admin;
  }
  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setOrderManager($orderManager)
  {
    $this->orderManager = $orderManager;
  }
  
  public function getOrderManager()
  {
    return $this->orderManager;
  }
  
  public function setPaymentsAnalyst($paymentsAnalyst)
  {
    $this->paymentsAnalyst = $paymentsAnalyst;
  }
  
  public function getPaymentsAnalyst()
  {
    return $this->paymentsAnalyst;
  }
  
  public function setPaymentsManager($paymentsManager)
  {
    $this->paymentsManager = $paymentsManager;
  }
  
  public function getPaymentsManager()
  {
    return $this->paymentsManager;
  }
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
  
  public function setReportingManager($reportingManager)
  {
    $this->reportingManager = $reportingManager;
  }
  
  public function getReportingManager()
  {
    return $this->reportingManager;
  }
}


class_alias(AccountUser::class, 'Google_Service_ShoppingContent_AccountUser');
