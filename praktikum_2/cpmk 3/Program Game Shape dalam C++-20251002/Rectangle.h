#ifndef RECTANGLE_H
#define RECTANGLE_H

#include "Shape.h"

class Rectangle : public Shape {
public:
    explicit Rectangle(const sf::Vector2f& position, const sf::Vector2f& size);

    void update(const sf::RenderWindow& window) override;
    void draw(sf::RenderWindow& window) const override;
    sf::FloatRect getBoundingBox() const override;

private:
    sf::RectangleShape shape;
};

#endif // RECTANGLE_H
