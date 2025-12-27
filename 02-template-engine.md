What is a template engine ?

A template engine is a package for generating dynamic HTML.

PHP is already a templating language itself.

There are few benefits to using a template engine :

* Easier for developers. ( frontend developers ).

Functions do not have access to variables defined outside of their scope.If we were to add the include statement from the controller , our template would have access to variables it shouldn't have access to in the first place.our template is completely isolated.

```php
public function home()
    {
        $secret = 'the template will not have access to this variable';
        $this->view->render('index.php', ['title' => 'Home Page']);
    }
```
