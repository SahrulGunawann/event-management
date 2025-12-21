<?php


namespace Google\Service\AndroidPublisher;

class ListAppRecoveriesResponse extends \Google\Collection
{
  protected $collection_key = 'recoveryActions';
  protected $recoveryActionsType = AppRecoveryAction::class;
  protected $recoveryActionsDataType = 'array';

  
  public function setRecoveryActions($recoveryActions)
  {
    $this->recoveryActions = $recoveryActions;
  }
  
  public function getRecoveryActions()
  {
    return $this->recoveryActions;
  }
}


class_alias(ListAppRecoveriesResponse::class, 'Google_Service_AndroidPublisher_ListAppRecoveriesResponse');
