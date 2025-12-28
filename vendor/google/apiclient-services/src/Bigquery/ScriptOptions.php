<?php


namespace Google\Service\Bigquery;

class ScriptOptions extends \Google\Model
{
  
  public const KEY_RESULT_STATEMENT_KEY_RESULT_STATEMENT_KIND_UNSPECIFIED = 'KEY_RESULT_STATEMENT_KIND_UNSPECIFIED';
  
  public const KEY_RESULT_STATEMENT_LAST = 'LAST';
  
  public const KEY_RESULT_STATEMENT_FIRST_SELECT = 'FIRST_SELECT';
  
  public $keyResultStatement;
  
  public $statementByteBudget;
  
  public $statementTimeoutMs;

  
  public function setKeyResultStatement($keyResultStatement)
  {
    $this->keyResultStatement = $keyResultStatement;
  }
  
  public function getKeyResultStatement()
  {
    return $this->keyResultStatement;
  }
  
  public function setStatementByteBudget($statementByteBudget)
  {
    $this->statementByteBudget = $statementByteBudget;
  }
  
  public function getStatementByteBudget()
  {
    return $this->statementByteBudget;
  }
  
  public function setStatementTimeoutMs($statementTimeoutMs)
  {
    $this->statementTimeoutMs = $statementTimeoutMs;
  }
  
  public function getStatementTimeoutMs()
  {
    return $this->statementTimeoutMs;
  }
}


class_alias(ScriptOptions::class, 'Google_Service_Bigquery_ScriptOptions');
