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

Understanding Output Buffering

```php
public function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        include "{$this->basePath}/{$template}";
    }
```

`include "path/template";`

This causes the templates to render on the browser.That may be fine for some situations, but it's not recommended.Sometimes , developers may want to manipulate the template further after retrieving it. Alternatively , we may want to perform additional actions after grabbing the template.We can achieve this behavior by using **output buffers.**

* Output buffers are an interesting feature of PHP, By default , PHP sends content directly to the browser as it processes your PHP code.
* It does not send the entire document all at once.If we wrote an echo statement , the message would appear in the browser. However , if we have more code, the message may appear before the rest of the code has been processed.I like to use the analogy of viewing a large image on the browser.Typically , browsers don't wait for the entire image to be downloaded.Large images are displayed as they're being downloaded.It is the same for PHP , this behavior may not always be desirable.In some cases, you may want to **wait for every line of PHP code to be executed**.After PHP is finished running , you can send the content all at once.That's possible with a feature called output buffering.
  * an Output Buffer instructs PHP not to send the document in bits and pieces, instead , the content will be stored in **memory**.After PHP is finished running, the content will be sent to the browser.However , we have the option of closing the output buffer.The content stored in memory can be stored in a variable as a string.As a result, we can return the string from the function.
  * Before we can use output buffers, let's verify this feature is enabled.PHP is a modular language.This sets it apart from a language like Javascript.We can enable or disable features from the language.
  * Output buffering is a feature that can be disabled.A majority of host providers enable this feature.Output buffering is considered part of the core language.However , you may encounter a hosting provider disabling this feature.
  * The best solution to enable this feature is to modify PHP's configuration files.Unfortunately, modifying configuration files is not always guaranted to work.Ultimately , host providers have the power to disable a feature altogether.Regardless , let's learn how to enable or disable output buffering.
