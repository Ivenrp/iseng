#ifndef CIRCLE_H
#define CIRCLE_H

#include "Shape.h"

class Circle : public Shape {
public:
    explicit Circle(const sf::Vector2f& position, float radius);

    void update(const sf::RenderWindow& window) override;
    void draw(sf::RenderWindow& window) const override;
    sf::FloatRect getBoundingBox() const override;

private:
    sf::CircleShape shape;
};

#endif // CIRCLE_H
