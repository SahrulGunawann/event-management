<?php


namespace Google\Service\AccessContextManager;

class CustomLevel extends \Google\Model
{
  protected $exprType = Expr::class;
  protected $exprDataType = '';

  
  public function setExpr(Expr $expr)
  {
    $this->expr = $expr;
  }
  
  public function getExpr()
  {
    return $this->expr;
  }
}


class_alias(CustomLevel::class, 'Google_Service_AccessContextManager_CustomLevel');
