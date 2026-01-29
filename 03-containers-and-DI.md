In HomeController.php

```php
class HomeController
{
    private TemplateEngine $view;
    public function __construct()
    {
        $this->view = new TemplateEngine(Paths::VIEW_PATH);
    }
    public function home()
    {
        echo $this->view->render('index.php', ['title' => 'Home Page']);
    }
}
```

Inside this class , we're instantiating the TemplateEngine class , This solution works , but it's not ideal.The HomeController class is not the only class that's going to render a page.Our application may have dozens of pages , which means multiple controllers.

**The problem:**

The class for rendering HTML must be accessible to all controllers.

Should the controller be responsible for creating an instance of the template engine class? the answer is NO.

**The Solution:** create a system to expose this class for the controllers.

A better solution would be *to pass on an instance* to **our controller**.the solution becomes clear.A system should be available for exposing this class to any controller that needs to render HTML.This type of system is referred to as **dependency injection.**

dependency is a design pattern for creating objects. , it's not specific for PHP.

**What is dependency injection ?**

A system that does two things; create instances and pass them on to our classes.

*ANALOGY*

* One day , you might want to go fishing , before heading out to the lake , you will need some *equipement* , you will need a boat , fishing  rod , and some bait.we would need to take the time to do research , buy the equipement , and catch some bait.It's a lot of work we need to do more things before going to fishing,* **this is life without dependency injection.***
* On the other hand , we can ***rent* **this equipement from a local shop.It's a hassle -free experience.we can go fishing right away.after we're done fishing , other people can use the same equipement.
* It's not our responsability to obtain the equipement.we simply ask for it , and we're good to go, this is life with dependency injection.
* we can apply analogy to programming world, whenever you writing code you will need dependency, typically dependencies are defined* **as classes*** where if we need an instance in PHP , we must constantly create new objects in our classes by writing the new keyword.If the object we're creating has some configuration options, we would need to add them in.Rather than creating instances in our controllers , **we can leverage dependency injection to automate this process.**

Technically, we don't have to use DI, global variable are another options, However , global variables are considered dangerous since they can be modified anywhere in our scripts.Variables are not guaranteed to store the same value throughout the lifetime of a program.

**What is a container?**

A container is an object containing instructions for creating instances of classes.That doesn't mean each class should have an instance readily available.Creating an instance out of a class consumes memory on our machine; To BE efficient , classes should only  be instantiated when they're needed.Luckily , that's the beauty of using a container.The container is smart enough to create instances as they're needed.

The job of the container is to store a list of instructions for creating instances.in the programming world, these instructions are referred  to as definitions.

Providing a list of definitions is the job of the application.

**Factory Design Pattern**

the job of the container is to create instances of classes that can be made available to other classes. in our definitions , we must provide instructions for creating a class.The question is, how do we provide instructions for creating an instance?

=> We do so with a function; the idea of creating an instance from a function is known as the factory design pattern, but why would we use a function to create an instance ? Wouldn't it be easier to create the instance and add it as the definition ? Truthfully, functions add another layer of complexity , but there's a good reason for that.Not every class immediately needs to be instantiated.every page in your application is different , therefore, it's possible for pages to have different dependencies.if an instance of the class is unnecessary , there isn't a reason for instance to exist. Instances of classes require memory on your server. By using functions , we can create instances at any moment by calling the function. Code inside functions aren't executed until the function is called.That's beneficial for our container , it doesn't need to store an instance, instead , we can write a factory function that will be executed by the container when an instance of a class is requested.

**Reflective programming**

the overall goal is to create an instance of the TemplateEngine class.After doing so , we must provide this instance to the HomeController class.We've provided the instructions for generating this class from within the container.As we know , the router is responsible for instantiating the controller.Therefore , during the process , we can use this opportunity to pass on the instances from the container to the controller.

- What dependencies does a class need?
  - in our case , we know that the HomeController needs an instance of the TemplateEngine class, However , not every controller is going to need an instance of this class.
    Sometimes , you may want to redirect visitors.Other times , you may want to handle file uploads.These types of actions are performed from within the controllers.In those cases , a TemplateEngine isn't necessary.To resolve this dilemma , we must be able to peek inside a class to know what it wants, However all we have the className.
    - This is where reflective programming can save the day.Let's imagine you were looking at yourself in the mirror.Mirrors provide a reflection of yourself.Being able to see a reflection of yourself allows you to put on makeup , shave your facial hair, or check you clothing.You can perform specific actions by being able to see yourself in the mirror.This analogy can be applied to programming.
    - Reflective programming is the ability for a program to look at itself.It's not a feature specific to PHP.Dozens of programming languages have this type of feature, but why ? Why would a program need to look at itself ? It's for the exact problem we're facing. Our container doesn't know what dependencies are required by the controller , therefore , it'll have to take a peek inside the class to understand what it wants.that's possible with reflective programming.

Validating classes

validate the class, which can sound strange.why should we validate ? keep in mind , not all classes are the same what if we have an abstract class ? as we know , abstract classes can't be instantiated , therefore , we shouldn't bother preparing dependencies.

Middleware

a function that can run before or after a controller has been executed.
